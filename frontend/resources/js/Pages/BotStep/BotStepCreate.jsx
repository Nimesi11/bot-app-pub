import Modal from "react-bootstrap/Modal";
import {Button, FormGroup} from "react-bootstrap";

export function BotStepCreate({ showModal, closeModal, setCreateName, setCreateDescription, storeNewStep }) {

    return <>
        <Modal show={showModal} onHide={closeModal} >
            <Modal.Header closeButton>
                <Modal.Title>Создание шага</Modal.Title>
            </Modal.Header>
            <Modal.Body>
                <FormGroup>
                    <label form="inputName">Название</label>
                    <input type="text" className="form-control" onChange={e => {setCreateName(e.target.value)}}/>
                </FormGroup>
                <FormGroup>
                    <label form="inputDescription">Описание</label>
                    <input type="text" className="form-control" onChange={e => {setCreateDescription(e.target.value)}}/>
                </FormGroup>
            </Modal.Body>
            <Modal.Footer>
                <Button variant="secondary" onClick={closeModal}>
                    Закрыть
                </Button>
                <Button variant="primary" onClick={() => storeNewStep()}>
                    Создать
                </Button>
            </Modal.Footer>
        </Modal>
    </>;
}