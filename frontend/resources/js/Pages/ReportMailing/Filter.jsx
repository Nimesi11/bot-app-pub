import styled from "styled-components";

import 'react-datepicker/dist/react-datepicker.css';
const Select = styled.select.attrs({as: 'select'})``
export const Container = styled.div`
  display: flex;
  flex-direction: column;
  align-items: center;
`;

export const StyledComponent = styled.div`
  /* Ваши стили для компонента */
  margin: 10px;
  padding: 20px;
  border: 1px solid #ccc;
`;


export function Filter({filters, setFilterBot, setDateTo, setDateFrom, setMailing, selectBot}) {
    const startDate = new Date();

    return (
        <div className="m-3">
            <div className="row">
                <div className="col">
                    <label className="form-label" htmlFor="inputToken">Бот:</label>
                    <Select className={'form-control'}
                            onChange={(e) => setFilterBot(parseInt(e.target.value, 10))}
                            required={true}>
                        <option key={'-1'} value={-1}></option>
                        {
                            filters.bots.map((bot, index) => {
                                return <option key={bot.id} value={bot.id}>{bot.name}</option>
                            })
                        }
                    </Select>
                </div>
                <div className="col">
                    <label className="form-label" htmlFor="inputToken">Рассылки:</label>
                    <Select className={'form-control'}
                            onChange={(e) => setMailing(parseInt(e.target.value, 10))}
                            required={true}>
                        <option key={'-1'} value={-1}></option>
                        {
                            filters.mailings.map((item, index) => {
                                if (parseInt(selectBot, 10) === parseInt(item.botId, 10)) {
                                    return item.mailings.map((mailing, index) => {
                                        return <option key={mailing.id} value={mailing.id}>{mailing.name}</option>
                                    })
                                } else {
                                    return [];
                                }
                            })
                        }
                    </Select>
                </div>
            </div>
            <br></br>
        </div>
    );
}