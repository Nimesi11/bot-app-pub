import {useState} from "react";
import Modal from "react-bootstrap/Modal";
import {Button} from "react-bootstrap";
import styled from "styled-components";

const FormGroup = styled.div.attrs({
    className: 'form-group'
})`
    margin-bottom: 6px;
`
const Select = styled.select.attrs({as: 'select'})``

export function BotReferralEditModal({
                                         showForm,
                                         closeAction,
                                         updateAction,
                                         editItem,
                                         tags
                                     }) {
    const [countReferral, setCountReferral] = useState(editItem.numberReferrals)
    const [balance, setBalance] = useState(editItem.balance)
    const [tag, setTag] = useState(editItem.ids.set_tag_id)

    return <Modal show={showForm} onHide={closeAction}>
        <Modal.Header closeButton>
            <Modal.Title>Редактировать</Modal.Title>
        </Modal.Header>
        <Modal.Body>
            <FormGroup>
                <label htmlFor="name">Пригласив</label>
                <input type="number" id="rewardLevel" value={countReferral}
                       onChange={(e) => setCountReferral(e.target.value)}
                />
            </FormGroup>
            <FormGroup>
                <label htmlFor="name">Баланс</label>
                <input type="number" id="rewardLevel" value={balance}
                       onChange={(e) => setBalance(e.target.value)}
                />
            </FormGroup>
            <FormGroup>
                <label htmlFor="name">Установить тег</label>
                <Select className={'form-control'}
                        onChange={(e) => setTag(parseInt(e.target.value, 10))}>
                    {
                        tags.map((item, index) => {
                            if (item.id === tag) {
                                return <option key={item.id} value={item.id} selected={true}>{item.name}</option>
                            } else {
                                return <option key={item.id} value={item.id}>{item.name}</option>
                            }
                        })
                    }
                </Select>
            </FormGroup>
        </Modal.Body>
        <Modal.Footer>
            <Button variant="secondary" onClick={closeAction}>
                Закрыть
            </Button>
            <Button variant="primary" onClick={() => updateAction(
                editItem.id,
                tag,
                countReferral,
                balance
            )}>
                Обновить
            </Button>
        </Modal.Footer>
    </Modal>;
}