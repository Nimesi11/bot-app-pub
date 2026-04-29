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

export function BotReferralCreateModal({
                                           showForm,
                                           closeAction,
                                           createAction,
                                           levels,
                                           types
                                       }) {

    const [level, setLevel] = useState(null)
    const [type, setType] = useState(null)
    const [value, setValue] = useState(null)

    return <Modal show={showForm} onHide={closeAction}>
        <Modal.Header closeButton>
            <Modal.Title>Добавить</Modal.Title>
        </Modal.Header>
        <Modal.Body>
            <FormGroup>
                <label htmlFor="name">Вознаграждение</label>
                <input type="number" id="rewardLevel" value={value}
                       onChange={(e) => setValue(e.target.value)}
                />
            </FormGroup>
            <FormGroup>
                <label htmlFor="name">Уровень</label>
                <Select className={'form-control'}
                        onChange={(e) => setLevel(parseInt(e.target.value, 10))}>
                    <option key={-1} value={null}></option>
                    {
                        levels.map((item, index) => {
                            if (item.id === level) {
                                return <option key={item.id} value={item.id} selected={true}>{item.name}</option>
                            } else {
                                return <option key={item.id} value={item.id}>{item.name}</option>
                            }
                        })
                    }
                </Select>
            </FormGroup>
            <FormGroup>
                <label htmlFor="name">Тип вознаграждения</label>
                <Select className={'form-control'}
                        onChange={(e) => setType(parseInt(e.target.value, 10))}>
                    <option key={-1} value={null}></option>
                    {
                        types.map((item, index) => {
                            if (item.id === type) {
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
            <Button variant="primary" onClick={() => createAction(
                level,
                type,
                value
            )}>
                Добавить
            </Button>
        </Modal.Footer>
    </Modal>;
}